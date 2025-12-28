<?php


namespace Google\Service\PaymentsResellerSubscription;

class ProductPayload extends \Google\Model
{
  protected $googleHomePayloadType = GoogleHomePayload::class;
  protected $googleHomePayloadDataType = '';
  protected $googleOnePayloadType = GoogleOnePayload::class;
  protected $googleOnePayloadDataType = '';
  protected $youtubePayloadType = YoutubePayload::class;
  protected $youtubePayloadDataType = '';

  
  public function setGoogleHomePayload(GoogleHomePayload $googleHomePayload)
  {
    $this->googleHomePayload = $googleHomePayload;
  }
  
  public function getGoogleHomePayload()
  {
    return $this->googleHomePayload;
  }
  
  public function setGoogleOnePayload(GoogleOnePayload $googleOnePayload)
  {
    $this->googleOnePayload = $googleOnePayload;
  }
  
  public function getGoogleOnePayload()
  {
    return $this->googleOnePayload;
  }
  
  public function setYoutubePayload(YoutubePayload $youtubePayload)
  {
    $this->youtubePayload = $youtubePayload;
  }
  
  public function getYoutubePayload()
  {
    return $this->youtubePayload;
  }
}


class_alias(ProductPayload::class, 'Google_Service_PaymentsResellerSubscription_ProductPayload');
