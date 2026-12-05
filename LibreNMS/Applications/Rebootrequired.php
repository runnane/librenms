<?php

namespace LibreNMS\Applications;

class Rebootrequired extends ApplicationDefinition
{
    public const string TYPE = 'rebootrequired';
    protected const ?string NAME = 'OS Reboot Required';

    protected const array GRAPHS = [
        'state' => 'OS Reboot Required',
    ];
}
