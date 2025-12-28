<?php


namespace Google\Service\Firestore;

class RunQueryResponse extends \Google\Model
{
  protected $documentType = Document::class;
  protected $documentDataType = '';
  
  public $done;
  protected $explainMetricsType = ExplainMetrics::class;
  protected $explainMetricsDataType = '';
  
  public $readTime;
  
  public $skippedResults;
  
  public $transaction;

  
  public function setDocument(Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setDone($done)
  {
    $this->done = $done;
  }
  
  public function getDone()
  {
    return $this->done;
  }
  
  public function setExplainMetrics(ExplainMetrics $explainMetrics)
  {
    $this->explainMetrics = $explainMetrics;
  }
  
  public function getExplainMetrics()
  {
    return $this->explainMetrics;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setSkippedResults($skippedResults)
  {
    $this->skippedResults = $skippedResults;
  }
  
  public function getSkippedResults()
  {
    return $this->skippedResults;
  }
  
  public function setTransaction($transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(RunQueryResponse::class, 'Google_Service_Firestore_RunQueryResponse');
