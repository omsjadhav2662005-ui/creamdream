const User = require('../models/User');

exports.register = async (req, res) => {
  try {
    const { username, phone, email } = req.body;
    if (!username || !phone || !email) {
      return res.status(400).json({ error: 'Username, phone and email are required' });
    }
    let user = await User.findOne({ $or: [{ phone }, { email }] });
    if (user) {
      return res.json({ user, isNew: false });
    }
    user = await User.create({ username, phone, email });
    res.status(201).json({ user, isNew: true });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.login = async (req, res) => {
  try {
    const { username, phone, email } = req.body;
    if (!username || !phone || !email) {
      return res.status(400).json({ error: 'Username, phone and email are required' });
    }
    const user = await User.findOne({ $or: [{ phone }, { email }] });
    if (!user) {
      return res.status(404).json({ error: 'User not found' });
    }
    res.json({ user });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.getUser = async (req, res) => {
  try {
    const user = await User.findById(req.params.id);
    if (!user) return res.status(404).json({ error: 'User not found' });
    res.json(user);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};
