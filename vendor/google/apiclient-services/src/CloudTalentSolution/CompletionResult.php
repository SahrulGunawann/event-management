<?php


namespace Google\Service\CloudTalentSolution;

class CompletionResult extends \Google\Model
{
  
  public const TYPE_COMPLETION_TYPE_UNSPECIFIED = 'COMPLETION_TYPE_UNSPECIFIED';
  
  public const TYPE_JOB_TITLE = 'JOB_TITLE';
  
  public const TYPE_COMPANY_NAME = 'COMPANY_NAME';
  
  public const TYPE_COMBINED = 'COMBINED';
  
  public $imageUri;
  
  public $suggestion;
  
  public $type;

  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setSuggestion($suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(CompletionResult::class, 'Google_Service_CloudTalentSolution_CompletionResult');
