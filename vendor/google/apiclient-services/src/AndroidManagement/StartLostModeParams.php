<?php


namespace Google\Service\AndroidManagement;

class StartLostModeParams extends \Google\Model
{
  
  public $lostEmailAddress;
  protected $lostMessageType = UserFacingMessage::class;
  protected $lostMessageDataType = '';
  protected $lostOrganizationType = UserFacingMessage::class;
  protected $lostOrganizationDataType = '';
  protected $lostPhoneNumberType = UserFacingMessage::class;
  protected $lostPhoneNumberDataType = '';
  protected $lostStreetAddressType = UserFacingMessage::class;
  protected $lostStreetAddressDataType = '';

  
  public function setLostEmailAddress($lostEmailAddress)
  {
    $this->lostEmailAddress = $lostEmailAddress;
  }
  
  public function getLostEmailAddress()
  {
    return $this->lostEmailAddress;
  }
  
  public function setLostMessage(UserFacingMessage $lostMessage)
  {
    $this->lostMessage = $lostMessage;
  }
  
  public function getLostMessage()
  {
    return $this->lostMessage;
  }
  
  public function setLostOrganization(UserFacingMessage $lostOrganization)
  {
    $this->lostOrganization = $lostOrganization;
  }
  
  public function getLostOrganization()
  {
    return $this->lostOrganization;
  }
  
  public function setLostPhoneNumber(UserFacingMessage $lostPhoneNumber)
  {
    $this->lostPhoneNumber = $lostPhoneNumber;
  }
  
  public function getLostPhoneNumber()
  {
    return $this->lostPhoneNumber;
  }
  
  public function setLostStreetAddress(UserFacingMessage $lostStreetAddress)
  {
    $this->lostStreetAddress = $lostStreetAddress;
  }
  
  public function getLostStreetAddress()
  {
    return $this->lostStreetAddress;
  }
}


class_alias(StartLostModeParams::class, 'Google_Service_AndroidManagement_StartLostModeParams');
