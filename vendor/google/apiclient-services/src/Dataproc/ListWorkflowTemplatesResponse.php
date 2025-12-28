<?php


namespace Google\Service\Dataproc;

class ListWorkflowTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $templatesType = WorkflowTemplate::class;
  protected $templatesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTemplates($templates)
  {
    $this->templates = $templates;
  }
  
  public function getTemplates()
  {
    return $this->templates;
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


class_alias(ListWorkflowTemplatesResponse::class, 'Google_Service_Dataproc_ListWorkflowTemplatesResponse');
