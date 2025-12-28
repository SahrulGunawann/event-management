<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRule extends \Google\Model
{
  
  public $allowAll;
  
  public $denyAll;
  
  public $enforce;
  protected $valuesType = GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRuleStringValues::class;
  protected $valuesDataType = '';

  
  public function setAllowAll($allowAll)
  {
    $this->allowAll = $allowAll;
  }
  
  public function getAllowAll()
  {
    return $this->allowAll;
  }
  
  public function setDenyAll($denyAll)
  {
    $this->denyAll = $denyAll;
  }
  
  public function getDenyAll()
  {
    return $this->denyAll;
  }
  
  public function setEnforce($enforce)
  {
    $this->enforce = $enforce;
  }
  
  public function getEnforce()
  {
    return $this->enforce;
  }
  
  public function setValues(GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRuleStringValues $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRule::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRule');
