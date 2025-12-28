<?php


namespace Google\Service\Transcoder;

class ListJobTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $jobTemplatesType = JobTemplate::class;
  protected $jobTemplatesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setJobTemplates($jobTemplates)
  {
    $this->jobTemplates = $jobTemplates;
  }
  
  public function getJobTemplates()
  {
    return $this->jobTemplates;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListJobTemplatesResponse::class, 'Google_Service_Transcoder_ListJobTemplatesResponse');
