<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1SearchDocumentsResponseMatchingDocument extends \Google\Collection
{
  protected $collection_key = 'matchedTokenPageIndices';
  protected $documentType = GoogleCloudContentwarehouseV1Document::class;
  protected $documentDataType = '';
  
  public $matchedTokenPageIndices;
  protected $qaResultType = GoogleCloudContentwarehouseV1QAResult::class;
  protected $qaResultDataType = '';
  
  public $searchTextSnippet;

  
  public function setDocument(GoogleCloudContentwarehouseV1Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setMatchedTokenPageIndices($matchedTokenPageIndices)
  {
    $this->matchedTokenPageIndices = $matchedTokenPageIndices;
  }
  
  public function getMatchedTokenPageIndices()
  {
    return $this->matchedTokenPageIndices;
  }
  
  public function setQaResult(GoogleCloudContentwarehouseV1QAResult $qaResult)
  {
    $this->qaResult = $qaResult;
  }
  
  public function getQaResult()
  {
    return $this->qaResult;
  }
  
  public function setSearchTextSnippet($searchTextSnippet)
  {
    $this->searchTextSnippet = $searchTextSnippet;
  }
  
  public function getSearchTextSnippet()
  {
    return $this->searchTextSnippet;
  }
}


class_alias(GoogleCloudContentwarehouseV1SearchDocumentsResponseMatchingDocument::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1SearchDocumentsResponseMatchingDocument');
