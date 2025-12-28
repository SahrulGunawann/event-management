<?php


namespace Google\Service\CloudSearch;

class UpdateBccRecipients extends \Google\Collection
{
  protected $collection_key = 'bccRecipients';
  protected $bccRecipientsType = Recipient::class;
  protected $bccRecipientsDataType = 'array';

  
  public function setBccRecipients($bccRecipients)
  {
    $this->bccRecipients = $bccRecipients;
  }
  
  public function getBccRecipients()
  {
    return $this->bccRecipients;
  }
}


class_alias(UpdateBccRecipients::class, 'Google_Service_CloudSearch_UpdateBccRecipients');
