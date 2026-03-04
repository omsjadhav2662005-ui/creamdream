const express = require('express');
const router = express.Router();
const productController = require('../controllers/productController');

router.get('/', productController.getAll);
router.get('/search', productController.search);
router.post('/', productController.create);
router.get('/:id', productController.getById);
router.delete('/:id', productController.delete);

module.exports = router;
