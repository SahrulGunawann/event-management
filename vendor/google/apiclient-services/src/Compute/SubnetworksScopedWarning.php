<?php


namespace Google\Service\Compute;

class SubnetworksScopedWarning extends \Google\Model
{
  
  public $scopeName;
  protected $warningType = SubnetworksScopedWarningWarning::class;
  protected $warningDataType = '';

  
  public function setScopeName($scopeName)
  {
    $this->scopeName = $scopeName;
  }
  
  public function getScopeName()
  {
    return $this->scopeName;
  }
  
  public function setWarning(SubnetworksScopedWarningWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(SubnetworksScopedWarning::class, 'Google_Service_Compute_SubnetworksScopedWarning');
