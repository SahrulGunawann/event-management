<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1Bot extends \Google\Model
{
  
  public const BOT_TYPE_BOT_TYPE_UNSPECIFIED = 'BOT_TYPE_UNSPECIFIED';
  
  public const BOT_TYPE_AI_AGENT = 'AI_AGENT';
  
  public const BOT_TYPE_CONTENT_SCRAPER = 'CONTENT_SCRAPER';
  
  public const BOT_TYPE_SEARCH_INDEXER = 'SEARCH_INDEXER';
  
  public $botType;
  
  public $name;

  
  public function setBotType($botType)
  {
    $this->botType = $botType;
  }
  
  public function getBotType()
  {
    return $this->botType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1Bot::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1Bot');
