<?php


namespace Google\Service\AndroidManagement;

class ComplianceRule extends \Google\Collection
{
  protected $collection_key = 'packageNamesToDisable';
  protected $apiLevelConditionType = ApiLevelCondition::class;
  protected $apiLevelConditionDataType = '';
  
  public $disableApps;
  protected $nonComplianceDetailConditionType = NonComplianceDetailCondition::class;
  protected $nonComplianceDetailConditionDataType = '';
  
  public $packageNamesToDisable;

  
  public function setApiLevelCondition(ApiLevelCondition $apiLevelCondition)
  {
    $this->apiLevelCondition = $apiLevelCondition;
  }
  
  public function getApiLevelCondition()
  {
    return $this->apiLevelCondition;
  }
  
  public function setDisableApps($disableApps)
  {
    $this->disableApps = $disableApps;
  }
  
  public function getDisableApps()
  {
    return $this->disableApps;
  }
  
  public function setNonComplianceDetailCondition(NonComplianceDetailCondition $nonComplianceDetailCondition)
  {
    $this->nonComplianceDetailCondition = $nonComplianceDetailCondition;
  }
  
  public function getNonComplianceDetailCondition()
  {
    return $this->nonComplianceDetailCondition;
  }
  
  public function setPackageNamesToDisable($packageNamesToDisable)
  {
    $this->packageNamesToDisable = $packageNamesToDisable;
  }
  
  public function getPackageNamesToDisable()
  {
    return $this->packageNamesToDisable;
  }
}


class_alias(ComplianceRule::class, 'Google_Service_AndroidManagement_ComplianceRule');
