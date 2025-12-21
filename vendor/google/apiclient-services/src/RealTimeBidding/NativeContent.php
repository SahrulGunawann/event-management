<?php


namespace Google\Service\RealTimeBidding;

class NativeContent extends \Google\Model
{
  
  public $advertiserName;
  protected $appIconType = Image::class;
  protected $appIconDataType = '';
  
  public $body;
  
  public $callToAction;
  
  public $clickLinkUrl;
  
  public $clickTrackingUrl;
  
  public $headline;
  protected $imageType = Image::class;
  protected $imageDataType = '';
  protected $logoType = Image::class;
  protected $logoDataType = '';
  
  public $priceDisplayText;
  
  public $starRating;
  
  public $videoUrl;
  
  public $videoVastXml;

  
  public function setAdvertiserName($advertiserName)
  {
    $this->advertiserName = $advertiserName;
  }
  
  public function getAdvertiserName()
  {
    return $this->advertiserName;
  }
  
  public function setAppIcon(Image $appIcon)
  {
    $this->appIcon = $appIcon;
  }
  
  public function getAppIcon()
  {
    return $this->appIcon;
  }
  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCallToAction($callToAction)
  {
    $this->callToAction = $callToAction;
  }
  
  public function getCallToAction()
  {
    return $this->callToAction;
  }
  
  public function setClickLinkUrl($clickLinkUrl)
  {
    $this->clickLinkUrl = $clickLinkUrl;
  }
  
  public function getClickLinkUrl()
  {
    return $this->clickLinkUrl;
  }
  
  public function setClickTrackingUrl($clickTrackingUrl)
  {
    $this->clickTrackingUrl = $clickTrackingUrl;
  }
  
  public function getClickTrackingUrl()
  {
    return $this->clickTrackingUrl;
  }
  
  public function setHeadline($headline)
  {
    $this->headline = $headline;
  }
  
  public function getHeadline()
  {
    return $this->headline;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setLogo(Image $logo)
  {
    $this->logo = $logo;
  }
  
  public function getLogo()
  {
    return $this->logo;
  }
  
  public function setPriceDisplayText($priceDisplayText)
  {
    $this->priceDisplayText = $priceDisplayText;
  }
  
  public function getPriceDisplayText()
  {
    return $this->priceDisplayText;
  }
  public function setStarRating($starRating)
  {
    $this->starRating = $starRating;
  }
  public function getStarRating()
  {
    return $this->starRating;
  }
  
  public function setVideoUrl($videoUrl)
  {
    $this->videoUrl = $videoUrl;
  }
  
  public function getVideoUrl()
  {
    return $this->videoUrl;
  }
  
  public function setVideoVastXml($videoVastXml)
  {
    $this->videoVastXml = $videoVastXml;
  }
  
  public function getVideoVastXml()
  {
    return $this->videoVastXml;
  }
}


class_alias(NativeContent::class, 'Google_Service_RealTimeBidding_NativeContent');
