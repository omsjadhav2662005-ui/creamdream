const express = require('express');
const router = express.Router();
const addressController = require('../controllers/addressController');

router.post('/add', addressController.add);
router.get('/:userId', addressController.getByUser);
router.delete('/delete/:id', addressController.delete);

module.exports = router;
