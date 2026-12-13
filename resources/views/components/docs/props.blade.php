{{--
    The props table for an x-ui component, read from its Blade file (Catalog), so it matches
    what the component accepts. <x-docs.props of="button" />
    except: prop names to leave out (checkbox, radio and toggle share x-ui.choice's props)
--}}
@props(['of', 'except' => []])
@php
    use Monospaced\DesignSystem\Catalog;
    $c = Catalog::component($of);
    if ($c) {
        $c['props'] = array_diff_key($c['props'], array_flip($except));
    }
    $format = fn ($v) => $v === null ? null : str_replace("'", '"', $v);
@endphp
@if ($c && $c['props'])
    <x-ui.table :label="'x-ui.'.$of.' props'" density="compact" class="docs-props">
        <thead>
            <tr><th scope="col">Prop</th><th scope="col">Default</th><th scope="col">Description</th></tr>
        </thead>
        <tbody>
            @foreach ($c['props'] as $name => $prop)
                <tr>
                    <td class="is-shrink"><code class="docs-prop">{{ Catalog::kebab($name) }}</code></td>
                    <td class="is-shrink">
                        @if ($prop['default'] === null)
                            <x-ui.badge variant="attention">Required</x-ui.badge>
                        @else
                            <code class="docs-default">{{ $format($prop['default']) }}</code>
                        @endif
                    </td>
                    <td class="docs-props__desc">{{ $prop['description'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
    @if ($c['aware'])
        <p class="docs-note">Inside <code>{{ array_key_exists('selected', $c['aware']) ? 'x-ui.choice-group' : 'x-ui.form-control' }}</code> it takes {{ collect(array_keys($c['aware']))->map(fn ($p) => Catalog::kebab($p))->join(', ', ' and ') }} from the field, or set them here.</p>
    @endif
    @if ($c['slots'])
        <p class="docs-note"><strong>Slots:</strong> {{ str_replace("\n", '; ', $c['slots']) }}</p>
    @endif
@endif
