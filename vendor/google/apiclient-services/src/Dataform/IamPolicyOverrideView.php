<?php


namespace Google\Service\Dataform;

class IamPolicyOverrideView extends \Google\Model
{
  protected $iamPolicyNameType = PolicyName::class;
  protected $iamPolicyNameDataType = '';
  
  public $isActive;

  
  public function setIamPolicyName(PolicyName $iamPolicyName)
  {
    $this->iamPolicyName = $iamPolicyName;
  }
  
  public function getIamPolicyName()
  {
    return $this->iamPolicyName;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
}


class_alias(IamPolicyOverrideView::class, 'Google_Service_Dataform_IamPolicyOverrideView');
