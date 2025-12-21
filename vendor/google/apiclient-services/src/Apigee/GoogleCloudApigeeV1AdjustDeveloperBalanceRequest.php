<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AdjustDeveloperBalanceRequest extends \Google\Model
{
  protected $adjustmentType = GoogleTypeMoney::class;
  protected $adjustmentDataType = '';

  
  public function setAdjustment(GoogleTypeMoney $adjustment)
  {
    $this->adjustment = $adjustment;
  }
  
  public function getAdjustment()
  {
    return $this->adjustment;
  }
}


class_alias(GoogleCloudApigeeV1AdjustDeveloperBalanceRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AdjustDeveloperBalanceRequest');
