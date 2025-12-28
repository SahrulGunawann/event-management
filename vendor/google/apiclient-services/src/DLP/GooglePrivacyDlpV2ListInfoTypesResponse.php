<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListInfoTypesResponse extends \Google\Collection
{
  protected $collection_key = 'infoTypes';
  protected $infoTypesType = GooglePrivacyDlpV2InfoTypeDescription::class;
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


class_alias(GooglePrivacyDlpV2ListInfoTypesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListInfoTypesResponse');
