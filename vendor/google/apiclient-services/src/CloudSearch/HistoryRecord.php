<?php


namespace Google\Service\CloudSearch;

class HistoryRecord extends \Google\Model
{
  protected $clientContextType = ClientContext::class;
  protected $clientContextDataType = '';
  protected $filterUpdateType = FilterUpdate::class;
  protected $filterUpdateDataType = '';
  protected $imapUpdateType = ImapUpdate::class;
  protected $imapUpdateDataType = '';
  protected $labelUpdateType = LabelUpdate::class;
  protected $labelUpdateDataType = '';
  protected $prefUpdateType = PrefUpdate::class;
  protected $prefUpdateDataType = '';
  
  public $recordId;
  protected $threadUpdateType = ThreadUpdate::class;
  protected $threadUpdateDataType = '';
  protected $transactionContextType = TransactionContext::class;
  protected $transactionContextDataType = '';
  protected $txnDebugInfoType = TransactionDebugInfo::class;
  protected $txnDebugInfoDataType = '';
  
  public $type;

  
  public function setClientContext(ClientContext $clientContext)
  {
    $this->clientContext = $clientContext;
  }
  
  public function getClientContext()
  {
    return $this->clientContext;
  }
  
  public function setFilterUpdate(FilterUpdate $filterUpdate)
  {
    $this->filterUpdate = $filterUpdate;
  }
  
  public function getFilterUpdate()
  {
    return $this->filterUpdate;
  }
  
  public function setImapUpdate(ImapUpdate $imapUpdate)
  {
    $this->imapUpdate = $imapUpdate;
  }
  
  public function getImapUpdate()
  {
    return $this->imapUpdate;
  }
  
  public function setLabelUpdate(LabelUpdate $labelUpdate)
  {
    $this->labelUpdate = $labelUpdate;
  }
  
  public function getLabelUpdate()
  {
    return $this->labelUpdate;
  }
  
  public function setPrefUpdate(PrefUpdate $prefUpdate)
  {
    $this->prefUpdate = $prefUpdate;
  }
  
  public function getPrefUpdate()
  {
    return $this->prefUpdate;
  }
  
  public function setRecordId($recordId)
  {
    $this->recordId = $recordId;
  }
  
  public function getRecordId()
  {
    return $this->recordId;
  }
  
  public function setThreadUpdate(ThreadUpdate $threadUpdate)
  {
    $this->threadUpdate = $threadUpdate;
  }
  
  public function getThreadUpdate()
  {
    return $this->threadUpdate;
  }
  
  public function setTransactionContext(TransactionContext $transactionContext)
  {
    $this->transactionContext = $transactionContext;
  }
  
  public function getTransactionContext()
  {
    return $this->transactionContext;
  }
  
  public function setTxnDebugInfo(TransactionDebugInfo $txnDebugInfo)
  {
    $this->txnDebugInfo = $txnDebugInfo;
  }
  
  public function getTxnDebugInfo()
  {
    return $this->txnDebugInfo;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(HistoryRecord::class, 'Google_Service_CloudSearch_HistoryRecord');
