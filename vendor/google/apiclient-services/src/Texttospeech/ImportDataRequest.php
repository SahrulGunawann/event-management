<?php


namespace Google\Service\Texttospeech;

class ImportDataRequest extends \Google\Model
{
  
  public $csvCloudStorageUri;

  
  public function setCsvCloudStorageUri($csvCloudStorageUri)
  {
    $this->csvCloudStorageUri = $csvCloudStorageUri;
  }
  
  public function getCsvCloudStorageUri()
  {
    return $this->csvCloudStorageUri;
  }
}


class_alias(ImportDataRequest::class, 'Google_Service_Texttospeech_ImportDataRequest');
