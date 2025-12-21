<?php


namespace Google\Service\CloudSearch;

class UpdateCcRecipients extends \Google\Collection
{
  protected $collection_key = 'ccRecipients';
  protected $ccRecipientsType = Recipient::class;
  protected $ccRecipientsDataType = 'array';

  
  public function setCcRecipients($ccRecipients)
  {
    $this->ccRecipients = $ccRecipients;
  }
  
  public function getCcRecipients()
  {
    return $this->ccRecipients;
  }
}


class_alias(UpdateCcRecipients::class, 'Google_Service_CloudSearch_UpdateCcRecipients');
