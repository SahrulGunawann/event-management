<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaClassifyContentRequestContext extends \Google\Model
{
  
  public $prompt;

  
  public function setPrompt($prompt)
  {
    $this->prompt = $prompt;
  }
  
  public function getPrompt()
  {
    return $this->prompt;
  }
}


class_alias(GoogleChecksAisafetyV1alphaClassifyContentRequestContext::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaClassifyContentRequestContext');
