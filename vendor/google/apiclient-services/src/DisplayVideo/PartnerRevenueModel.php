<?php


namespace Google\Service\DisplayVideo;

class PartnerRevenueModel extends \Google\Model
{
  
  public const MARKUP_TYPE_PARTNER_REVENUE_MODEL_MARKUP_TYPE_UNSPECIFIED = 'PARTNER_REVENUE_MODEL_MARKUP_TYPE_UNSPECIFIED';
  
  public const MARKUP_TYPE_PARTNER_REVENUE_MODEL_MARKUP_TYPE_CPM = 'PARTNER_REVENUE_MODEL_MARKUP_TYPE_CPM';
  
  public const MARKUP_TYPE_PARTNER_REVENUE_MODEL_MARKUP_TYPE_MEDIA_COST_MARKUP = 'PARTNER_REVENUE_MODEL_MARKUP_TYPE_MEDIA_COST_MARKUP';
  
  public const MARKUP_TYPE_PARTNER_REVENUE_MODEL_MARKUP_TYPE_TOTAL_MEDIA_COST_MARKUP = 'PARTNER_REVENUE_MODEL_MARKUP_TYPE_TOTAL_MEDIA_COST_MARKUP';
  
  public $markupAmount;
  
  public $markupType;

  
  public function setMarkupAmount($markupAmount)
  {
    $this->markupAmount = $markupAmount;
  }
  
  public function getMarkupAmount()
  {
    return $this->markupAmount;
  }
  
  public function setMarkupType($markupType)
  {
    $this->markupType = $markupType;
  }
  
  public function getMarkupType()
  {
    return $this->markupType;
  }
}


class_alias(PartnerRevenueModel::class, 'Google_Service_DisplayVideo_PartnerRevenueModel');
