<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1ProductPayload extends \Google\Model
{
  protected $googleHomePayloadType = GoogleCloudPaymentsResellerSubscriptionV1GoogleHomePayload::class;
  protected $googleHomePayloadDataType = '';
  protected $googleOnePayloadType = GoogleCloudPaymentsResellerSubscriptionV1GoogleOnePayload::class;
  protected $googleOnePayloadDataType = '';
  protected $youtubePayloadType = GoogleCloudPaymentsResellerSubscriptionV1YoutubePayload::class;
  protected $youtubePayloadDataType = '';

  
  public function setGoogleHomePayload(GoogleCloudPaymentsResellerSubscriptionV1GoogleHomePayload $googleHomePayload)
  {
    $this->googleHomePayload = $googleHomePayload;
  }
  
  public function getGoogleHomePayload()
  {
    return $this->googleHomePayload;
  }
  
  public function setGoogleOnePayload(GoogleCloudPaymentsResellerSubscriptionV1GoogleOnePayload $googleOnePayload)
  {
    $this->googleOnePayload = $googleOnePayload;
  }
  
  public function getGoogleOnePayload()
  {
    return $this->googleOnePayload;
  }
  
  public function setYoutubePayload(GoogleCloudPaymentsResellerSubscriptionV1YoutubePayload $youtubePayload)
  {
    $this->youtubePayload = $youtubePayload;
  }
  
  public function getYoutubePayload()
  {
    return $this->youtubePayload;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1ProductPayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1ProductPayload');
