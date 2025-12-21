<?php


namespace Google\Service\Dataflow;

class SendWorkerMessagesResponse extends \Google\Collection
{
  protected $collection_key = 'workerMessageResponses';
  protected $workerMessageResponsesType = WorkerMessageResponse::class;
  protected $workerMessageResponsesDataType = 'array';

  
  public function setWorkerMessageResponses($workerMessageResponses)
  {
    $this->workerMessageResponses = $workerMessageResponses;
  }
  
  public function getWorkerMessageResponses()
  {
    return $this->workerMessageResponses;
  }
}


class_alias(SendWorkerMessagesResponse::class, 'Google_Service_Dataflow_SendWorkerMessagesResponse');
