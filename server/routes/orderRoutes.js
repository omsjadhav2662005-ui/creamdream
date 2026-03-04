const express = require('express');
const router = express.Router();
const orderController = require('../controllers/orderController');

router.post('/place', orderController.place);
router.get('/user/:userId', orderController.getByUser);
router.get('/', orderController.getAll);
router.put('/:id/status', orderController.updateStatus);

module.exports = router;
