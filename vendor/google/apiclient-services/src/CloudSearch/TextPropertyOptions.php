<?php


namespace Google\Service\CloudSearch;

class TextPropertyOptions extends \Google\Model
{
  protected $operatorOptionsType = TextOperatorOptions::class;
  protected $operatorOptionsDataType = '';
  protected $retrievalImportanceType = RetrievalImportance::class;
  protected $retrievalImportanceDataType = '';

  
  public function setOperatorOptions(TextOperatorOptions $operatorOptions)
  {
    $this->operatorOptions = $operatorOptions;
  }
  
  public function getOperatorOptions()
  {
    return $this->operatorOptions;
  }
  
  public function setRetrievalImportance(RetrievalImportance $retrievalImportance)
  {
    $this->retrievalImportance = $retrievalImportance;
  }
  
  public function getRetrievalImportance()
  {
    return $this->retrievalImportance;
  }
}


class_alias(TextPropertyOptions::class, 'Google_Service_CloudSearch_TextPropertyOptions');
