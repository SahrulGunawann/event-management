<?php


namespace Google\Service\Iam;

class AuditData extends \Google\Model
{
  protected $policyDeltaType = PolicyDelta::class;
  protected $policyDeltaDataType = '';
  public $policyDelta;

  
  public function setPolicyDelta(PolicyDelta $policyDelta)
  {
    $this->policyDelta = $policyDelta;
  }
  
  public function getPolicyDelta()
  {
    return $this->policyDelta;
  }
}


class_alias(AuditData::class, 'Google_Service_Iam_AuditData');
