<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TableOptions extends \Google\Collection
{
  protected $collection_key = 'identifyingFields';
  protected $identifyingFieldsType = GooglePrivacyDlpV2FieldId::class;
  protected $identifyingFieldsDataType = 'array';

  
  public function setIdentifyingFields($identifyingFields)
  {
    $this->identifyingFields = $identifyingFields;
  }
  
  public function getIdentifyingFields()
  {
    return $this->identifyingFields;
  }
}


class_alias(GooglePrivacyDlpV2TableOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2TableOptions');
