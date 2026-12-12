<?php

// Prepended to the examples by scripts/include/test.sh only: TCPDF draws the QR code masks with rand(),
// a fixed seed gives the same PDF at each generation, so the results of the PHP versions can be compared.
mt_srand(42);
