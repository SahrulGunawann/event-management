<?php


namespace Google\Service\HangoutsChat;

class HostAppDataSourceMarkup extends \Google\Model
{
  protected $chatDataSourceType = ChatClientDataSourceMarkup::class;
  protected $chatDataSourceDataType = '';
  protected $workflowDataSourceType = WorkflowDataSourceMarkup::class;
  protected $workflowDataSourceDataType = '';

  
  public function setChatDataSource(ChatClientDataSourceMarkup $chatDataSource)
  {
    $this->chatDataSource = $chatDataSource;
  }
  
  public function getChatDataSource()
  {
    return $this->chatDataSource;
  }
  
  public function setWorkflowDataSource(WorkflowDataSourceMarkup $workflowDataSource)
  {
    $this->workflowDataSource = $workflowDataSource;
  }
  
  public function getWorkflowDataSource()
  {
    return $this->workflowDataSource;
  }
}


class_alias(HostAppDataSourceMarkup::class, 'Google_Service_HangoutsChat_HostAppDataSourceMarkup');
