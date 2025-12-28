<?php


namespace Google\Service\ToolResults;

class Outcome extends \Google\Model
{
  
  public const SUMMARY_unset = 'unset';
  
  public const SUMMARY_success = 'success';
  
  public const SUMMARY_failure = 'failure';
  
  public const SUMMARY_inconclusive = 'inconclusive';
  
  public const SUMMARY_skipped = 'skipped';
  
  public const SUMMARY_flaky = 'flaky';
  protected $failureDetailType = FailureDetail::class;
  protected $failureDetailDataType = '';
  protected $inconclusiveDetailType = InconclusiveDetail::class;
  protected $inconclusiveDetailDataType = '';
  protected $skippedDetailType = SkippedDetail::class;
  protected $skippedDetailDataType = '';
  protected $successDetailType = SuccessDetail::class;
  protected $successDetailDataType = '';
  
  public $summary;

  
  public function setFailureDetail(FailureDetail $failureDetail)
  {
    $this->failureDetail = $failureDetail;
  }
  
  public function getFailureDetail()
  {
    return $this->failureDetail;
  }
  
  public function setInconclusiveDetail(InconclusiveDetail $inconclusiveDetail)
  {
    $this->inconclusiveDetail = $inconclusiveDetail;
  }
  
  public function getInconclusiveDetail()
  {
    return $this->inconclusiveDetail;
  }
  
  public function setSkippedDetail(SkippedDetail $skippedDetail)
  {
    $this->skippedDetail = $skippedDetail;
  }
  
  public function getSkippedDetail()
  {
    return $this->skippedDetail;
  }
  
  public function setSuccessDetail(SuccessDetail $successDetail)
  {
    $this->successDetail = $successDetail;
  }
  
  public function getSuccessDetail()
  {
    return $this->successDetail;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(Outcome::class, 'Google_Service_ToolResults_Outcome');
