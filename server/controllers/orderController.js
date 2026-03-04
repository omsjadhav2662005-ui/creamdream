const Order = require('../models/Order');
const Cart = require('../models/Cart');

exports.place = async (req, res) => {
  try {
    const { userId, deliveryAddress } = req.body;
    if (!userId || !deliveryAddress) {
      return res.status(400).json({ error: 'userId and deliveryAddress are required' });
    }
    const cartItems = await Cart.find({ userId }).populate('productId');
    if (!cartItems.length) {
      return res.status(400).json({ error: 'Cart is empty' });
    }
    const products = cartItems.map(item => ({
      productId: item.productId._id,
      name: item.productId.name,
      price: item.productId.price,
      quantity: item.quantity
    }));
    const totalAmount = products.reduce((sum, p) => sum + p.price * p.quantity, 0);
    const order = await Order.create({
      userId,
      products,
      totalAmount,
      deliveryAddress: {
        addressLine: deliveryAddress.addressLine,
        city: deliveryAddress.city,
        state: deliveryAddress.state,
        pincode: deliveryAddress.pincode
      },
      status: 'Placed'
    });
    await Cart.deleteMany({ userId });
    res.status(201).json(order);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.getByUser = async (req, res) => {
  try {
    const orders = await Order.find({ userId: req.params.userId }).sort({ createdAt: -1 });
    res.json(orders);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.getAll = async (req, res) => {
  try {
    const orders = await Order.find().populate('userId', 'username phone email').sort({ createdAt: -1 });
    res.json(orders);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.updateStatus = async (req, res) => {
  try {
    const order = await Order.findByIdAndUpdate(req.params.id, { status: req.body.status }, { new: true });
    if (!order) return res.status(404).json({ error: 'Order not found' });
    res.json(order);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};
