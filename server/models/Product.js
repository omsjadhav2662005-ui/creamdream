const mongoose = require('mongoose');

const productSchema = new mongoose.Schema({
  name: { type: String, required: true },
  category: { type: String, required: true },
  type: { type: String, required: true },
  flavour: { type: String, required: true },
  price: { type: Number, required: true },
  actualPrice: { type: Number, required: true },
  offer: { type: Number, default: 0 },
  imageUrl: { type: String, default: '' },
  description: { type: String, default: '' }
}, { timestamps: true });

module.exports = mongoose.model('Product', productSchema);
