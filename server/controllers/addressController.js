const Address = require('../models/Address');

exports.add = async (req, res) => {
  try {
    const { userId, addressLine, city, state, pincode } = req.body;
    if (!userId || !addressLine || !city || !state || !pincode) {
      return res.status(400).json({ error: 'All address fields are required' });
    }
    const address = await Address.create({ userId, addressLine, city, state, pincode });
    res.status(201).json(address);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.getByUser = async (req, res) => {
  try {
    const addresses = await Address.find({ userId: req.params.userId });
    res.json(addresses);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};

exports.delete = async (req, res) => {
  try {
    await Address.findByIdAndDelete(req.params.id);
    res.json({ message: 'Address deleted' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
};
