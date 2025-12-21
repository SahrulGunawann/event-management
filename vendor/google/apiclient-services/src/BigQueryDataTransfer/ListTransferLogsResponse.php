<?php


namespace Google\Service\BigQueryDataTransfer;

class ListTransferLogsResponse extends \Google\Collection
{
  protected $collection_key = 'transferMessages';
  
  public $nextPageToken;
  protected $transferMessagesType = TransferMessage::class;
  protected $transferMessagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransferMessages($transferMessages)
  {
    $this->transferMessages = $transferMessages;
  }
  
  public function getTransferMessages()
  {
    return $this->transferMessages;
  }
}


class_alias(ListTransferLogsResponse::class, 'Google_Service_BigQueryDataTransfer_ListTransferLogsResponse');
