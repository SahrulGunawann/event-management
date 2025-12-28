<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ErrorsErrorDetails extends \Google\Model
{
  protected $quotaErrorDetailsType = GoogleAdsSearchads360V0ErrorsQuotaErrorDetails::class;
  protected $quotaErrorDetailsDataType = '';
  
  public $unpublishedErrorCode;

  
  public function setQuotaErrorDetails(GoogleAdsSearchads360V0ErrorsQuotaErrorDetails $quotaErrorDetails)
  {
    $this->quotaErrorDetails = $quotaErrorDetails;
  }
  
  public function getQuotaErrorDetails()
  {
    return $this->quotaErrorDetails;
  }
  
  public function setUnpublishedErrorCode($unpublishedErrorCode)
  {
    $this->unpublishedErrorCode = $unpublishedErrorCode;
  }
  
  public function getUnpublishedErrorCode()
  {
    return $this->unpublishedErrorCode;
  }
}


class_alias(GoogleAdsSearchads360V0ErrorsErrorDetails::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ErrorsErrorDetails');
