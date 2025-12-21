<?php


namespace Google\Service\CloudSearch;

class BotResponse extends \Google\Model
{
  protected $botIdType = UserId::class;
  protected $botIdDataType = '';
  
  public $requiredAction;
  
  public $responseType;
  
  public $setupUrl;

  
  public function setBotId(UserId $botId)
  {
    $this->botId = $botId;
  }
  
  public function getBotId()
  {
    return $this->botId;
  }
  
  public function setRequiredAction($requiredAction)
  {
    $this->requiredAction = $requiredAction;
  }
  
  public function getRequiredAction()
  {
    return $this->requiredAction;
  }
  
  public function setResponseType($responseType)
  {
    $this->responseType = $responseType;
  }
  
  public function getResponseType()
  {
    return $this->responseType;
  }
  
  public function setSetupUrl($setupUrl)
  {
    $this->setupUrl = $setupUrl;
  }
  
  public function getSetupUrl()
  {
    return $this->setupUrl;
  }
}


class_alias(BotResponse::class, 'Google_Service_CloudSearch_BotResponse');
