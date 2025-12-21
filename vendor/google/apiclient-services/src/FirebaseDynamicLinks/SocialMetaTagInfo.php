<?php


namespace Google\Service\FirebaseDynamicLinks;

class SocialMetaTagInfo extends \Google\Model
{
  
  public $socialDescription;
  
  public $socialImageLink;
  
  public $socialTitle;

  
  public function setSocialDescription($socialDescription)
  {
    $this->socialDescription = $socialDescription;
  }
  
  public function getSocialDescription()
  {
    return $this->socialDescription;
  }
  
  public function setSocialImageLink($socialImageLink)
  {
    $this->socialImageLink = $socialImageLink;
  }
  
  public function getSocialImageLink()
  {
    return $this->socialImageLink;
  }
  
  public function setSocialTitle($socialTitle)
  {
    $this->socialTitle = $socialTitle;
  }
  
  public function getSocialTitle()
  {
    return $this->socialTitle;
  }
}


class_alias(SocialMetaTagInfo::class, 'Google_Service_FirebaseDynamicLinks_SocialMetaTagInfo');
