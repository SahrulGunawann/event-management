<?php


namespace Google\Service\Compute;

class PacketMirroringsScopedList extends \Google\Collection
{
  protected $collection_key = 'packetMirrorings';
  protected $packetMirroringsType = PacketMirroring::class;
  protected $packetMirroringsDataType = 'array';
  protected $warningType = PacketMirroringsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setPacketMirrorings($packetMirrorings)
  {
    $this->packetMirrorings = $packetMirrorings;
  }
  
  public function getPacketMirrorings()
  {
    return $this->packetMirrorings;
  }
  
  public function setWarning(PacketMirroringsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(PacketMirroringsScopedList::class, 'Google_Service_Compute_PacketMirroringsScopedList');
