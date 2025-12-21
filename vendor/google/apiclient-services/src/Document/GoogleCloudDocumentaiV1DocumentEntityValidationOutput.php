<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentEntityValidationOutput extends \Google\Collection
{
  protected $collection_key = 'validationResults';
  
  public $passAllRules;
  protected $validationResultsType = GoogleCloudDocumentaiV1DocumentEntityValidationOutputValidationResult::class;
  protected $validationResultsDataType = 'array';

  
  public function setPassAllRules($passAllRules)
  {
    $this->passAllRules = $passAllRules;
  }
  
  public function getPassAllRules()
  {
    return $this->passAllRules;
  }
  
  public function setValidationResults($validationResults)
  {
    $this->validationResults = $validationResults;
  }
  
  public function getValidationResults()
  {
    return $this->validationResults;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentEntityValidationOutput::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentEntityValidationOutput');
