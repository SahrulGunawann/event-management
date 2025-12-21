<?php


namespace Google\Service\ChecksService;

class PrivacyPolicy extends \Google\Model
{
  
  public $htmlContent;
  
  public $name;
  
  public $privacyPolicyUri;
  
  public $score;
  
  public $websiteUri;

  
  public function setHtmlContent($htmlContent)
  {
    $this->htmlContent = $htmlContent;
  }
  
  public function getHtmlContent()
  {
    return $this->htmlContent;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivacyPolicyUri($privacyPolicyUri)
  {
    $this->privacyPolicyUri = $privacyPolicyUri;
  }
  
  public function getPrivacyPolicyUri()
  {
    return $this->privacyPolicyUri;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setWebsiteUri($websiteUri)
  {
    $this->websiteUri = $websiteUri;
  }
  
  public function getWebsiteUri()
  {
    return $this->websiteUri;
  }
}


class_alias(PrivacyPolicy::class, 'Google_Service_ChecksService_PrivacyPolicy');
