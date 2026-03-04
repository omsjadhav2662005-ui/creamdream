const Cart = require('../models/Cart');
const Product = require('../models/Product');

exports.add = async (req, res) => {
  try {
    const { userId, productId, quantity } = req.body;
    if (!userId || !productId) {
      return res.status(400).json({ error: 'userId and productId are required' });
    }
    let item = await Cart.findOne({ userId, productId });
    const qty = quantity || 1;
    if (item) {
      item.quantity += qty;
      await item.save();
    } else {
      item = await Cart.create({ userId, productId, quantity: qty });
    }
    const cart = await Cart.find({ userId }).populate('productId');
    res.json(cart);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.getByUser = async (req, res) => {
  try {
    const cart = await Cart.find({ userId: req.params.userId }).populate('productId');
    res.json(cart);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.remove = async (req, res) => {
  try {
    await Cart.findByIdAndDelete(req.params.id);
    res.json({ message: 'Item removed from cart' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.updateQuantity = async (req, res) => {
  try {
    const { quantity } = req.body;
    const item = await Cart.findByIdAndUpdate(req.params.id, { quantity }, { new: true }).populate('productId');
    if (!item) return res.status(404).json({ error: 'Cart item not found' });
    res.json(item);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};
