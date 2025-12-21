<?php


namespace Google\Service\ShoppingContent;

class RenderProductIssuesRequestPayload extends \Google\Model
{
  
  public const CONTENT_OPTION_CONTENT_OPTION_UNSPECIFIED = 'CONTENT_OPTION_UNSPECIFIED';
  
  public const CONTENT_OPTION_PRE_RENDERED_HTML = 'PRE_RENDERED_HTML';
  
  public const USER_INPUT_ACTION_OPTION_USER_INPUT_ACTION_RENDERING_OPTION_UNSPECIFIED = 'USER_INPUT_ACTION_RENDERING_OPTION_UNSPECIFIED';
  
  public const USER_INPUT_ACTION_OPTION_REDIRECT_TO_MERCHANT_CENTER = 'REDIRECT_TO_MERCHANT_CENTER';
  
  public const USER_INPUT_ACTION_OPTION_BUILT_IN_USER_INPUT_ACTIONS = 'BUILT_IN_USER_INPUT_ACTIONS';
  
  public $contentOption;
  
  public $userInputActionOption;

  
  public function setContentOption($contentOption)
  {
    $this->contentOption = $contentOption;
  }
  
  public function getContentOption()
  {
    return $this->contentOption;
  }
  
  public function setUserInputActionOption($userInputActionOption)
  {
    $this->userInputActionOption = $userInputActionOption;
  }
  
  public function getUserInputActionOption()
  {
    return $this->userInputActionOption;
  }
}


class_alias(RenderProductIssuesRequestPayload::class, 'Google_Service_ShoppingContent_RenderProductIssuesRequestPayload');
