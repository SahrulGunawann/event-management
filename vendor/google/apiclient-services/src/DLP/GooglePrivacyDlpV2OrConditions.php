<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OrConditions extends \Google\Model
{
  
  public $minAge;
  
  public $minRowCount;

  
  public function setMinAge($minAge)
  {
    $this->minAge = $minAge;
  }
  
  public function getMinAge()
  {
    return $this->minAge;
  }
  
  public function setMinRowCount($minRowCount)
  {
    $this->minRowCount = $minRowCount;
  }
  
  public function getMinRowCount()
  {
    return $this->minRowCount;
  }
}


class_alias(GooglePrivacyDlpV2OrConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2OrConditions');
