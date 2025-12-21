<?php


namespace Google\Service\Vision;

class ImportProductSetsGcsSource extends \Google\Model
{
  
  public $csvFileUri;

  
  public function setCsvFileUri($csvFileUri)
  {
    $this->csvFileUri = $csvFileUri;
  }
  
  public function getCsvFileUri()
  {
    return $this->csvFileUri;
  }
}


class_alias(ImportProductSetsGcsSource::class, 'Google_Service_Vision_ImportProductSetsGcsSource');
