<?php
namespace GT\Input\InputData\Datum;

class FileUpload extends AbstractFileUpload {
	public function getError():int {
		// This class ALWAYS returns UPLOAD_ERR_OK, due to failed uploads
		// being represented by another class, FailedFileUpload.
		return UPLOAD_ERR_OK;
	}
}
