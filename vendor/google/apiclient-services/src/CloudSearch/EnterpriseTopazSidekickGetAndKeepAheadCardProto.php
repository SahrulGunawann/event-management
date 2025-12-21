<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickGetAndKeepAheadCardProto extends \Google\Model
{
  protected $declinedEventsType = EnterpriseTopazSidekickGetAndKeepAheadCardProtoDeclinedEvents::class;
  protected $declinedEventsDataType = '';
  protected $mentionedDocumentsType = EnterpriseTopazSidekickDocumentPerCategoryList::class;
  protected $mentionedDocumentsDataType = '';
  protected $sharedDocumentsType = EnterpriseTopazSidekickDocumentPerCategoryList::class;
  protected $sharedDocumentsDataType = '';

  
  public function setDeclinedEvents(EnterpriseTopazSidekickGetAndKeepAheadCardProtoDeclinedEvents $declinedEvents)
  {
    $this->declinedEvents = $declinedEvents;
  }
  
  public function getDeclinedEvents()
  {
    return $this->declinedEvents;
  }
  
  public function setMentionedDocuments(EnterpriseTopazSidekickDocumentPerCategoryList $mentionedDocuments)
  {
    $this->mentionedDocuments = $mentionedDocuments;
  }
  
  public function getMentionedDocuments()
  {
    return $this->mentionedDocuments;
  }
  
  public function setSharedDocuments(EnterpriseTopazSidekickDocumentPerCategoryList $sharedDocuments)
  {
    $this->sharedDocuments = $sharedDocuments;
  }
  
  public function getSharedDocuments()
  {
    return $this->sharedDocuments;
  }
}


class_alias(EnterpriseTopazSidekickGetAndKeepAheadCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickGetAndKeepAheadCardProto');
