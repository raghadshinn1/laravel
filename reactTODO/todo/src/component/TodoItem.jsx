export default function TodoItem({ todo, onToggle, onDelete }) {
    return (
        <div className="todo-item">
            <input
                type="checkbox"
                checked={todo.completed}
                //بنمرر ال id لل parent component .. app
                onChange={() => onToggle(todo.id)} 
            />
            <span className={todo.completed ? 'completed' : ''}>{todo.text}</span>
            <button onClick={() => onDelete(todo.id)}>Delete</button> 
        </div>
    );
}