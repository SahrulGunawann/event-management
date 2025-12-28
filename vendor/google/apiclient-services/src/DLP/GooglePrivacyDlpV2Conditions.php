<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Conditions extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = GooglePrivacyDlpV2Condition::class;
  protected $conditionsDataType = 'array';

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
}


class_alias(GooglePrivacyDlpV2Conditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2Conditions');
