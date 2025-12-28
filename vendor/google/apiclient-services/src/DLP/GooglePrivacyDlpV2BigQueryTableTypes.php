<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BigQueryTableTypes extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $types;

  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GooglePrivacyDlpV2BigQueryTableTypes::class, 'Google_Service_DLP_GooglePrivacyDlpV2BigQueryTableTypes');
