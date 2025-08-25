<?php
// Placeholder webhook/payment callback OkeConnect.
// Validasi signature, update status order, kurangi stok, dsb.
http_response_code(200);
echo json_encode(['ok'=>true]);
