<?php


namespace Google\Service\CloudSearch;

class UpdateToRecipients extends \Google\Collection
{
  protected $collection_key = 'toRecipients';
  protected $toRecipientsType = Recipient::class;
  protected $toRecipientsDataType = 'array';

  
  public function setToRecipients($toRecipients)
  {
    $this->toRecipients = $toRecipients;
  }
  
  public function getToRecipients()
  {
    return $this->toRecipients;
  }
}


class_alias(UpdateToRecipients::class, 'Google_Service_CloudSearch_UpdateToRecipients');
