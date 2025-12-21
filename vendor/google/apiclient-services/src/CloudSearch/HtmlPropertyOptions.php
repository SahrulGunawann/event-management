<?php


namespace Google\Service\CloudSearch;

class HtmlPropertyOptions extends \Google\Model
{
  protected $operatorOptionsType = HtmlOperatorOptions::class;
  protected $operatorOptionsDataType = '';
  protected $retrievalImportanceType = RetrievalImportance::class;
  protected $retrievalImportanceDataType = '';

  
  public function setOperatorOptions(HtmlOperatorOptions $operatorOptions)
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


class_alias(HtmlPropertyOptions::class, 'Google_Service_CloudSearch_HtmlPropertyOptions');
