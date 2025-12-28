<?php


namespace Google\Service\Iam;

class GoogleIamV1LoggingAuditData extends \Google\Model
{
  protected $policyDeltaType = GoogleIamV1PolicyDelta::class;
  protected $policyDeltaDataType = '';

  
  public function setPolicyDelta(GoogleIamV1PolicyDelta $policyDelta)
  {
    $this->policyDelta = $policyDelta;
  }
  
  public function getPolicyDelta()
  {
    return $this->policyDelta;
  }
}


class_alias(GoogleIamV1LoggingAuditData::class, 'Google_Service_Iam_GoogleIamV1LoggingAuditData');
