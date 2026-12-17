<?php

// This file is part of mh.gallery
// Copyright (C) 2023-2026 maxhaesslein
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
// See the file LICENSE.md for more details.

if( ! $core ) exit;

$image = $core->route->get('image');
$args = $core->route->get('args');

// release session lock before generating the image, so parallel requests are not blocked
session_write_close();

if( ! $image->output($args) ) { // output the image; if this fails, show an error:
	_e('could not load image');
}
