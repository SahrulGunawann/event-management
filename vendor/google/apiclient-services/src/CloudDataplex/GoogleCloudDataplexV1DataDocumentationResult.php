<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDocumentationResult extends \Google\Model
{
  protected $tableResultType = GoogleCloudDataplexV1DataDocumentationResultTableResult::class;
  protected $tableResultDataType = '';

  
  public function setTableResult(GoogleCloudDataplexV1DataDocumentationResultTableResult $tableResult)
  {
    $this->tableResult = $tableResult;
  }
  
  public function getTableResult()
  {
    return $this->tableResult;
  }
}


class_alias(GoogleCloudDataplexV1DataDocumentationResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDocumentationResult');
