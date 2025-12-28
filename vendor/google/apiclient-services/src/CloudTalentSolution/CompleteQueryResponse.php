<?php


namespace Google\Service\CloudTalentSolution;

class CompleteQueryResponse extends \Google\Collection
{
  protected $collection_key = 'completionResults';
  protected $completionResultsType = CompletionResult::class;
  protected $completionResultsDataType = 'array';
  protected $metadataType = ResponseMetadata::class;
  protected $metadataDataType = '';

  
  public function setCompletionResults($completionResults)
  {
    $this->completionResults = $completionResults;
  }
  
  public function getCompletionResults()
  {
    return $this->completionResults;
  }
  
  public function setMetadata(ResponseMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(CompleteQueryResponse::class, 'Google_Service_CloudTalentSolution_CompleteQueryResponse');
