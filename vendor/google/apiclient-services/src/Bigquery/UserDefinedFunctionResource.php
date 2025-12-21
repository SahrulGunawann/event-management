<?php


namespace Google\Service\Bigquery;

class UserDefinedFunctionResource extends \Google\Model
{
  
  public $inlineCode;
  
  public $resourceUri;

  
  public function setInlineCode($inlineCode)
  {
    $this->inlineCode = $inlineCode;
  }
  
  public function getInlineCode()
  {
    return $this->inlineCode;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
}


class_alias(UserDefinedFunctionResource::class, 'Google_Service_Bigquery_UserDefinedFunctionResource');
