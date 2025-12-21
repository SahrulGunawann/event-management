<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ExcludeInfoTypes extends \Google\Collection
{
  protected $collection_key = 'infoTypes';
  protected $infoTypesType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypesDataType = 'array';

  
  public function setInfoTypes($infoTypes)
  {
    $this->infoTypes = $infoTypes;
  }
  
  public function getInfoTypes()
  {
    return $this->infoTypes;
  }
}


class_alias(GooglePrivacyDlpV2ExcludeInfoTypes::class, 'Google_Service_DLP_GooglePrivacyDlpV2ExcludeInfoTypes');
