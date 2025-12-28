<?php


namespace Google\Service\Vision;

class ImportProductSetsInputConfig extends \Google\Model
{
  protected $gcsSourceType = ImportProductSetsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setGcsSource(ImportProductSetsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportProductSetsInputConfig::class, 'Google_Service_Vision_ImportProductSetsInputConfig');
