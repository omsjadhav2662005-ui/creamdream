const express = require('express');
const router = express.Router();
const cartController = require('../controllers/cartController');

router.post('/add', cartController.add);
router.get('/:userId', cartController.getByUser);
router.delete('/remove/:id', cartController.remove);
router.put('/:id', cartController.updateQuantity);

module.exports = router;
