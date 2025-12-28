<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAgendaGroupCardProto extends \Google\Collection
{
  protected $collection_key = 'agendaItem';
  protected $agendaItemType = EnterpriseTopazSidekickAgendaItem::class;
  protected $agendaItemDataType = 'array';
  protected $contextType = EnterpriseTopazSidekickAgendaGroupCardProtoContext::class;
  protected $contextDataType = '';
  protected $currentAgendaItemType = EnterpriseTopazSidekickAgendaItem::class;
  protected $currentAgendaItemDataType = '';

  
  public function setAgendaItem($agendaItem)
  {
    $this->agendaItem = $agendaItem;
  }
  
  public function getAgendaItem()
  {
    return $this->agendaItem;
  }
  
  public function setContext(EnterpriseTopazSidekickAgendaGroupCardProtoContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setCurrentAgendaItem(EnterpriseTopazSidekickAgendaItem $currentAgendaItem)
  {
    $this->currentAgendaItem = $currentAgendaItem;
  }
  
  public function getCurrentAgendaItem()
  {
    return $this->currentAgendaItem;
  }
}


class_alias(EnterpriseTopazSidekickAgendaGroupCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAgendaGroupCardProto');
