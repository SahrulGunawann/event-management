<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickShareMeetingDocsCardProto extends \Google\Collection
{
  protected $collection_key = 'document';
  protected $documentType = EnterpriseTopazSidekickCommonDocument::class;
  protected $documentDataType = 'array';
  protected $eventType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $eventDataType = '';

  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setEvent(EnterpriseTopazSidekickAgendaEntry $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
}


class_alias(EnterpriseTopazSidekickShareMeetingDocsCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickShareMeetingDocsCardProto');
