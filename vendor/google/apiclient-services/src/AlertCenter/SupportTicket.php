<?php


namespace Google\Service\AlertCenter;

class SupportTicket extends \Google\Model
{
  
  public $ticketId;
  
  public $ticketUrl;

  
  public function setTicketId($ticketId)
  {
    $this->ticketId = $ticketId;
  }
  
  public function getTicketId()
  {
    return $this->ticketId;
  }
  
  public function setTicketUrl($ticketUrl)
  {
    $this->ticketUrl = $ticketUrl;
  }
  
  public function getTicketUrl()
  {
    return $this->ticketUrl;
  }
}


class_alias(SupportTicket::class, 'Google_Service_AlertCenter_SupportTicket');
