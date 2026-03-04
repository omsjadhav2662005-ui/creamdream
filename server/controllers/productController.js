const Product = require('../models/Product');

exports.getAll = async (req, res) => {
  try {
    let query = {};
    if (req.query.type) query.type = req.query.type;
    if (req.query.category) query.category = req.query.category;
    if (req.query.flavour) query.flavour = req.query.flavour;
    if (req.query.minPrice || req.query.maxPrice) {
      query.price = {};
      if (req.query.minPrice) query.price.$gte = Number(req.query.minPrice);
      if (req.query.maxPrice) query.price.$lte = Number(req.query.maxPrice);
    }
    const products = await Product.find(query);
    res.json(products);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.search = async (req, res) => {
  try {
    const keyword = req.query.keyword || '';
    const products = await Product.find({
      $or: [
        { name: { $regex: keyword, $options: 'i' } },
        { flavour: { $regex: keyword, $options: 'i' } },
        { category: { $regex: keyword, $options: 'i' } }
      ]
    });
    res.json(products);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.getById = async (req, res) => {
  try {
    const product = await Product.findById(req.params.id);
    if (!product) return res.status(404).json({ error: 'Product not found' });
    res.json(product);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.create = async (req, res) => {
  try {
    const { name, category, type, flavour, price, actualPrice, offer, imageUrl, description } = req.body;
    if (!name || !category || !type || !flavour || price == null) {
      return res.status(400).json({ error: 'name, category, type, flavour, price are required' });
    }
    const product = await Product.create({
      name,
      category,
      type,
      flavour,
      price: Number(price),
      actualPrice: actualPrice != null ? Number(actualPrice) : Number(price),
      offer: offer != null ? Number(offer) : 0,
      imageUrl: imageUrl || '',
      description: description || ''
    });
    res.status(201).json(product);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.delete = async (req, res) => {
  try {
    const product = await Product.findByIdAndDelete(req.params.id);
    if (!product) return res.status(404).json({ error: 'Product not found' });
    res.json({ message: 'Product deleted' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};
