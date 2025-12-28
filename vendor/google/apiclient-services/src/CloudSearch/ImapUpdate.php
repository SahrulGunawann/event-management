<?php


namespace Google\Service\CloudSearch;

class ImapUpdate extends \Google\Model
{
  protected $imapUidsReassignType = ImapUidsReassign::class;
  protected $imapUidsReassignDataType = '';

  
  public function setImapUidsReassign(ImapUidsReassign $imapUidsReassign)
  {
    $this->imapUidsReassign = $imapUidsReassign;
  }
  
  public function getImapUidsReassign()
  {
    return $this->imapUidsReassign;
  }
}


class_alias(ImapUpdate::class, 'Google_Service_CloudSearch_ImapUpdate');
