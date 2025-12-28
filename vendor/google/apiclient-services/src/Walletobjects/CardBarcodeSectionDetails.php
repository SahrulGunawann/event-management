<?php


namespace Google\Service\Walletobjects;

class CardBarcodeSectionDetails extends \Google\Model
{
  protected $firstBottomDetailType = BarcodeSectionDetail::class;
  protected $firstBottomDetailDataType = '';
  protected $firstTopDetailType = BarcodeSectionDetail::class;
  protected $firstTopDetailDataType = '';
  protected $secondTopDetailType = BarcodeSectionDetail::class;
  protected $secondTopDetailDataType = '';

  
  public function setFirstBottomDetail(BarcodeSectionDetail $firstBottomDetail)
  {
    $this->firstBottomDetail = $firstBottomDetail;
  }
  
  public function getFirstBottomDetail()
  {
    return $this->firstBottomDetail;
  }
  
  public function setFirstTopDetail(BarcodeSectionDetail $firstTopDetail)
  {
    $this->firstTopDetail = $firstTopDetail;
  }
  
  public function getFirstTopDetail()
  {
    return $this->firstTopDetail;
  }
  
  public function setSecondTopDetail(BarcodeSectionDetail $secondTopDetail)
  {
    $this->secondTopDetail = $secondTopDetail;
  }
  
  public function getSecondTopDetail()
  {
    return $this->secondTopDetail;
  }
}


class_alias(CardBarcodeSectionDetails::class, 'Google_Service_Walletobjects_CardBarcodeSectionDetails');
