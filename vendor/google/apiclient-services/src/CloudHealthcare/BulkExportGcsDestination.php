<?php


namespace Google\Service\CloudHealthcare;

class BulkExportGcsDestination extends \Google\Model
{
  
  public $uriPrefix;

  
  public function setUriPrefix($uriPrefix)
  {
    $this->uriPrefix = $uriPrefix;
  }
  
  public function getUriPrefix()
  {
    return $this->uriPrefix;
  }
}


class_alias(BulkExportGcsDestination::class, 'Google_Service_CloudHealthcare_BulkExportGcsDestination');
