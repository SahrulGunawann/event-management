<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1GoogleHomePayload extends \Google\Model
{
  
  public $attachedToGoogleStructure;
  
  public $partnerStructureId;

  
  public function setAttachedToGoogleStructure($attachedToGoogleStructure)
  {
    $this->attachedToGoogleStructure = $attachedToGoogleStructure;
  }
  
  public function getAttachedToGoogleStructure()
  {
    return $this->attachedToGoogleStructure;
  }
  
  public function setPartnerStructureId($partnerStructureId)
  {
    $this->partnerStructureId = $partnerStructureId;
  }
  
  public function getPartnerStructureId()
  {
    return $this->partnerStructureId;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1GoogleHomePayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1GoogleHomePayload');
