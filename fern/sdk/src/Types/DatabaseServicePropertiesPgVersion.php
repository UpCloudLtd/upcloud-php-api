<?php

namespace Upcloud\Types;

enum DatabaseServicePropertiesPgVersion: string
{
    case Fifteen = "15";
    case Sixteen = "16";
    case Seventeen = "17";
    case Eighteen = "18";
    case Nineteen = "19";
}
