<tr>
    <td>{{ $stagiaire->cin }}</td>
    <td>{{ $stagiaire->nom }} {{ $stagiaire->prenom }}</td>
    <td>
        <button class="action-btn" onclick="window.location.href='{{ route('stagiaire.show', $stagiaire->id) }}'">
            <i class="fas fa-eye"></i> Voir
        </button>
    </td>
</tr>